(function () {
  function hexToRgb(h) {
    return [parseInt(h.slice(1, 3), 16) / 255, parseInt(h.slice(3, 5), 16) / 255, parseInt(h.slice(5, 7), 16) / 255];
  }

  function initTerrain(cv) {
    var seed = parseFloat(cv.dataset.seed || 0) * 37.7;
    var pitch = parseFloat(cv.dataset.pitch || -4);
    var fog = hexToRgb(cv.dataset.fog || '#EEDDC8');
    var gl = cv.getContext('webgl', { antialias: true, alpha: true });
    if (!gl) return;

    // --- Bruit pour générer le relief ---
    var hash = function (x, y) { var s = Math.sin(x * 127.1 + y * 311.7 + seed) * 43758.5453; return s - Math.floor(s); };
    var noise = function (x, y) {
      var ix = Math.floor(x), iy = Math.floor(y), fx = x - ix, fy = y - iy;
      var u = fx * fx * (3 - 2 * fx), v = fy * fy * (3 - 2 * fy);
      var a = hash(ix, iy), b = hash(ix + 1, iy), c = hash(ix, iy + 1), d = hash(ix + 1, iy + 1);
      return a + (b - a) * u + (c - a) * v + (a - b - c + d) * u * v;
    };
    var fbm = function (x, y) { var s = 0, a = 1, f = 1; for (var i = 0; i < 5; i++) { s += a * noise(x * f, y * f); a *= .5; f *= 2.03; } return s / 1.94; };
    var vx = function (z) { return Math.sin(z * .03) * 12; };
    var H = function (x, z) {
      var k = Math.min(1, Math.abs(x - vx(z)) / 42);
      var r = 1 - Math.abs(noise(x * .02 + 7, z * .02) * 2 - 1);
      return Math.pow(fbm(x * .022, z * .022), 1.5) * (5 + k * k * 58) + r * k * 10;
    };

    // --- Couleurs selon l'altitude (palette Oxygène) ---
    var G1 = hexToRgb('#55602A'), G2 = hexToRgb('#6B7330'), S = hexToRgb('#AA8A66'),
        R1 = hexToRgb('#7A5B48'), R2 = hexToRgb('#4E3428'), W = hexToRgb('#F7EBDD');

    // --- Construction du maillage en triangles ---
    var pos = [], nor = [], col = [], st = 3.4;
    for (var z = 40; z > -440; z -= st) {
      for (var x = -200; x < 200; x += st) {
        var p = [[x, H(x, z), z], [x + st, H(x + st, z), z], [x, H(x, z - st), z - st], [x + st, H(x + st, z - st), z - st]];
        [[0, 2, 1], [1, 2, 3]].forEach(function (t) {
          var a = p[t[0]], b = p[t[1]], c = p[t[2]];
          var u = [b[0] - a[0], b[1] - a[1], b[2] - a[2]], v = [c[0] - a[0], c[1] - a[1], c[2] - a[2]];
          var n = [u[1] * v[2] - u[2] * v[1], u[2] * v[0] - u[0] * v[2], u[0] * v[1] - u[1] * v[0]];
          var l = Math.hypot(n[0], n[1], n[2]) || 1; n = [n[0] / l, n[1] / l, n[2] / l];
          if (n[1] < 0) n = [-n[0], -n[1], -n[2]];
          var h = (a[1] + b[1] + c[1]) / 3, j = hash(a[0], a[2]) * .08;
          var cl = h < 7 ? (j > .04 ? G1 : G2) : h < 18 ? (n[1] > .82 ? G2 : S) : h < 34 ? (n[1] > .78 ? S : R1) : (n[1] > .62 ? W : R2);
          [a, b, c].forEach(function (q) {
            pos.push(q[0], q[1], q[2]); nor.push(n[0], n[1], n[2]);
            col.push(cl[0] + j - .04, cl[1] + j - .04, cl[2] + j - .04);
          });
        });
      }
    }

    // --- Shaders (programmes exécutés par la carte graphique) ---
    var sh = function (type, src) { var s = gl.createShader(type); gl.shaderSource(s, src); gl.compileShader(s); return s; };
    var pr = gl.createProgram();
    gl.attachShader(pr, sh(gl.VERTEX_SHADER, 'attribute vec3 p;attribute vec3 n;attribute vec3 c;uniform mat4 P;uniform mat4 V;varying vec3 vc;varying vec3 vn;varying float vd;void main(){vec4 e=V*vec4(p,1.);vd=length(e.xyz);vc=c;vn=n;gl_Position=P*e;}'));
    gl.attachShader(pr, sh(gl.FRAGMENT_SHADER, 'precision mediump float;varying vec3 vc;varying vec3 vn;varying float vd;uniform vec3 F;uniform vec3 L;void main(){float d=max(dot(normalize(vn),L),0.)*.75+.36;float f=smoothstep(50.,330.,vd);gl_FragColor=vec4(mix(vc*d,F,f),1.);}'));
    gl.linkProgram(pr);
    if (!gl.getProgramParameter(pr, gl.LINK_STATUS)) return;
    gl.useProgram(pr);
    var buf = function (data, name) {
      var b = gl.createBuffer(); gl.bindBuffer(gl.ARRAY_BUFFER, b);
      gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(data), gl.STATIC_DRAW);
      var loc = gl.getAttribLocation(pr, name); gl.enableVertexAttribArray(loc);
      gl.vertexAttribPointer(loc, 3, gl.FLOAT, false, 0, 0);
    };
    buf(pos, 'p'); buf(nor, 'n'); buf(col, 'c');
    var count = pos.length / 3;
    var uP = gl.getUniformLocation(pr, 'P'), uV = gl.getUniformLocation(pr, 'V');
    gl.uniform3fv(gl.getUniformLocation(pr, 'F'), fog);
    var L = [-.55, .6, -.58], ll = Math.hypot(L[0], L[1], L[2]);
    gl.uniform3fv(gl.getUniformLocation(pr, 'L'), L.map(function (v) { return v / ll; }));
    gl.enable(gl.DEPTH_TEST);
    cv.classList.add('is-ready'); // masque l'image de secours

    // --- Souris et animation ---
    var mx = 0, my = 0, t0 = performance.now();
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.addEventListener('mousemove', function (e) { mx = e.clientX / innerWidth * 2 - 1; my = e.clientY / innerHeight * 2 - 1; }, { passive: true });

    function draw() {
      requestAnimationFrame(draw);
      var r = cv.getBoundingClientRect();
      if (r.bottom < 0 || r.top > innerHeight) return; // pas visible : on ne calcule rien
      var dpr = Math.min(devicePixelRatio || 1, 1.5), w = Math.round(cv.clientWidth * dpr), h = Math.round(cv.clientHeight * dpr);
      if (!w || !h) return;
      if (cv.width !== w || cv.height !== h) { cv.width = w; cv.height = h; }
      gl.viewport(0, 0, w, h); gl.clearColor(0, 0, 0, 0); gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);

      var t = reduce ? 0 : (performance.now() - t0) / 1000;
      var sp = Math.max(0, Math.min(1.2, -r.top / Math.max(400, r.height)));
      var ez = 30 - sp * 110 - (Math.sin(t * .045) * .5 + .5) * 26;
      var ex = vx(ez) + Math.sin(t * .09) * 5 + mx * 7;
      var ey = Math.max(H(ex, ez) + 10, 30 - sp * 6 - my * 4);
      var tz = ez - 110, tx = vx(tz) * .8 + mx * 10, ty = ey - pitch - my * 4;

      var f = 1 / Math.tan(25 * Math.PI / 180), a = w / h, n = .5, fa = 500;
      gl.uniformMatrix4fv(uP, false, [f / a, 0, 0, 0, 0, f, 0, 0, 0, 0, (fa + n) / (n - fa), -1, 0, 0, 2 * fa * n / (n - fa), 0]);
      var zx = ex - tx, zy = ey - ty, zz = ez - tz, l = Math.hypot(zx, zy, zz); zx /= l; zy /= l; zz /= l;
      var xx = zz, xz = -zx; l = Math.hypot(xx, xz); xx /= l; xz /= l;
      var yx = zy * xz, yy = zz * xx - zx * xz, yz = -zy * xx;
      gl.uniformMatrix4fv(uV, false, [xx, yx, zx, 0, 0, yy, zy, 0, xz, yz, zz, 0, -(xx * ex + xz * ez), -(yx * ex + yy * ey + yz * ez), -(zx * ex + zy * ey + zz * ez), 1]);
      gl.drawArrays(gl.TRIANGLES, 0, count);
    }
    draw();
  }

  document.querySelectorAll('canvas[data-terrain]').forEach(initTerrain);
})();